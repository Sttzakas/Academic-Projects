
//Java original Libraries
import java.io.IOException;
import java.util.Arrays;
import java.util.Map;

//Extra Libraries 
import org.apache.http.HttpHost ;
import org.elasticsearch.action.search.SearchRequest;
import org.elasticsearch.action.search.SearchResponse;
import org.elasticsearch.client.RequestOptions;
import org.elasticsearch.client.RestClient ;
import org.elasticsearch.client.RestHighLevelClient ;
import org.elasticsearch.index.query.QueryBuilder;
import org.elasticsearch.index.query.QueryBuilders;
import org.elasticsearch.search.SearchHit;
import org.elasticsearch.search.builder.SearchSourceBuilder;

public class Elastic 
{
	public RestHighLevelClient client ;
	
	public Elastic()
	{
		
		this.client = new RestHighLevelClient(
				RestClient.builder(new HttpHost("localhost", 9200, "http"))) ;
		
	}
	
	//Er 1 : request to index,erotisi default (se desc basi hits i apantisi),match apotelesmaton me String emfanisi ton matched
	//Output apo request : 
	// map:[category=<val>, isbn=<val>, book_title=<val>, book_author=<val>, year_of_publication=<val>, publisher=<val>, summary=<val>]
	public void makeGetRequestEr1(String Index,String searchString) throws IOException
	{
		//make
		SearchRequest searchRequest = new SearchRequest();
		searchRequest.indices(Index) ;
		SearchSourceBuilder searchSourceBuilder = new SearchSourceBuilder() ;
		searchSourceBuilder.query( QueryBuilders.multiMatchQuery(searchString)) ;
		searchRequest.source(searchSourceBuilder);
		Map<String, Object> map=null ;
		
		
		//response DEFAULT search
		SearchResponse searchResponse=null ;
		searchResponse=client.search(searchRequest,RequestOptions.DEFAULT) ;
		
		if(searchResponse.getHits().getTotalHits() > 0)
		{
			SearchHit[] searchHit = searchResponse.getHits().getHits() ;
			for(SearchHit hit: searchHit)
			{
				map=hit.getSourceAsMap() ;
				String output = "map:"+Arrays.toString(map.entrySet().toArray()) ;
				//String match 
				String writer;
				boolean category,isbn,book_title,book_author,year_of_publication,publisher,summary ;
				boolean catWrite,isbnWrite,bookTiWrite,bookAutWrite,yearWrite,publisherWrite,summaryWrite ;
				category=isbn=book_title=book_author=year_of_publication=publisher=summary=false ;
				catWrite=isbnWrite=bookTiWrite=bookAutWrite=yearWrite=publisherWrite=summaryWrite=false ;
				for(int i = 0 ; i < output.length() ; i++)
				{
					if(output.charAt(i)=='=' )
					{
						if(category==false)
						{
							catWrite = true ;
							category = true ;
						}
						else if(isbn==false)
						{
							isbnWrite = true ;
							isbn = true ;
						}
						else if(book_title==false)
						{
							bookTiWrite = true ;
							book_title = true ;
						}
						else if(book_author==false)
						{
							bookAutWrite = true ;
							book_author = true ;
						}
						else if(year_of_publication==false)
						{
							yearWrite = true ;
							year_of_publication = true ;
						}
						else if(publisher==false)
						{
							publisherWrite = true ;
							publisher = true ;
						}
						else
						{
							summaryWrite = true ;
							summary = true ;
						}
					}
					else if(output.charAt(i)==' ' && output.charAt(i-1)==',')
					{
						if(catWrite)
						{
							catWrite = false ;
							if(writer.equals(searchString))
							{
								System.out.println(output) ;
								break ;
							}
						}
						else if(isbnWrite)
						{
							isbnWrite = false ;
							if(writer.equals(searchString))
							{
								System.out.println(output) ;
								break ;
							}
						}
						else if(bookTiWrite)
						{
							bookTiWrite = false ;
							if(writer.equals(searchString))
							{
								System.out.println(output) ;
								break ;
							}
						}
						else if(bookAutWrite)
						{
							bookAutWrite = false ;
							if(writer.equals(searchString))
							{
								System.out.println(output) ;
								break ;
							}
						}
						else if(yearWrite)
						{
							yearWrite = false ;
							if(writer.equals(searchString))
							{
								System.out.println(output) ;
								break ;
							}
						}
						else if(publisherWrite)
						{
							publisherWrite = false ;
							if(writer.equals(searchString))
							{
								System.out.println(output) ;
								break ;
							}
						}
						else
						{
							summaryWrite = false ;
							if(writer.equals(searchString))
							{
								System.out.println(output) ;
								break ;
							}
						}
					}
					else
					{
						if(catWrite||isbnWrite||bookTiWrite||bookAutWrite||yearWrite||publisherWrite||summaryWrite)
						{
							writer = writer+output.charAt(i) ;
						}
					}
				}
			}
		}
		else
		{
			System.out.println("Term doesnot exist in specified index") ;
		}
	}
}
