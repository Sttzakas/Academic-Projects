
import java.util.Random ;

public class Deck 
{
	Card[] card,passedCards  ;      
	Random random = new Random() ;
	int passedCounter,runningCount,trueCount,decksLeft ;
	
	public Deck() 
	{
		this.decksLeft = 8 ;
		this.runningCount = 0 ;
		this.trueCount = 0 ;
		this.passedCards = new Card[1] ;
		this.passedCounter = 0 ;
		int[] counter1 = { 1,2,3,4,5,6,7,8,9,10,11,12,13 } ;
		int counter2 = 0 ;
		int counter3 = 0 ;
		this.card = new Card[416] ; // 6 Decks Deck
		for(int i = 0 ; i < this.card.length ; i++)
		{
			if(counter2 == 0 ) //Kardia
			{
				this.card[i] = new Card(counter1[counter3],Card.sxima.KARDIA) ;
			}
			else if(counter2 == 1) //Rombos
			{
				this.card[i] = new Card(counter1[counter3],Card.sxima.ROMBOS) ;
			}
			else if(counter2 == 2) //TRfili
			{
				this.card[i] = new Card(counter1[counter3],Card.sxima.TRIFILI) ;
			}
			else //To Allo
			{
				this.card[i] = new Card(counter1[counter3],Card.sxima.TOALLO) ;
			}
			counter3++ ;
			if(counter3 == 13)
			{
				counter3 = 0 ;
				counter2++ ;
			}
		}
	}
	
	public void Shuffle()
	{
		Card swaper ;
		int second ;
		for(int i = 0 ; i < card.length ; i++)
		{
			second = this.random.nextInt(card.length) ;
			swaper = card[i] ;
			card[i] = card[second] ;
			card[second] = swaper ;
		}
	}
	
	public Card Draw()
	{
		Card[] PassedCards = passedCards ;
		Card toreturn = card[card.length-1] ;
		this.passedCounter++ ;
		this.passedCards = new Card[passedCounter] ;
		if(PassedCards.length == 0)
		{
			this.passedCards[0] = toreturn ;
		}
		else
		{
			for(int i = 0 ; i < PassedCards.length ; i++)
				this.passedCards[i] = PassedCards[i] ;
			this.passedCards[passedCounter-1] = toreturn ;
		}
		Card[] Card = new Card[card.length-1] ;
		for(int i = 0 ; i < Card.length ; i++)
			Card[i] = card[i] ;
		this.card = Card ;
		
		if(passedCards.length < 52)
		{	
			this.decksLeft = 8 ;
		}
		else if(passedCards.length>=52 && passedCards.length<104)
		{
			this.decksLeft = 7 ;
		}
		else if(passedCards.length>=104 && passedCards.length<156)
		{
			this.decksLeft = 6 ;
		}
		else if(passedCards.length>=156 && passedCards.length<208)
		{
			this.decksLeft = 5 ;
		}
		else if(passedCards.length>=208 && passedCards.length<260)
		{
			this.decksLeft = 4 ;
		}
		else if(passedCards.length>=260 && passedCards.length<312)
		{
			this.decksLeft = 3 ;
		}
		else if(passedCards.length>=312 && passedCards.length<364)
		{
			this.decksLeft = 2 ;
		}
		else
		{
			this.decksLeft = 1 ;
		}
		
		if(toreturn.getCount() == 10 || toreturn.getCount() == 1)
		{
			this.runningCount-- ;
			this.trueCount = runningCount / decksLeft ;
		}
		else if(toreturn.getCount() >= 2 && toreturn.getCount() <= 6)
		{
			this.runningCount++ ;
			this.trueCount = runningCount / decksLeft ;
		}
		else
		{
			
		}
		return toreturn ;
	}
	
	public void possibleNextDraw(int YourCount,int YouNeed)
	{
		System.out.println();
		System.out.printf("\nTotally there are %d Cards that have passed \n",passedCards.length) ;
		System.out.printf("There are %d Cards left in the Deck \n",card.length) ;
		int c1,c2,c3,c4,c5,c6,c7,c8,c9,c10,c11,c12,c13 ;
		c1=c2=c3=c4=c5=c6=c7=c8=c9=c10=c11=c12=c13=0 ;
		System.out.printf("There are %d Decks Left\n",decksLeft) ;
		System.out.printf("Running Count : %d\tTrue Count : %d\n",runningCount,trueCount) ;
		if(runningCount >= 10)
		{
			System.out.println("Deck is HOT") ;
		}
		else if(trueCount >= 2)
		{
			System.out.println("This round is gonna be GOOD") ;
		}
		else
		{
			System.out.println("Decks is cool") ;
		}
		for(int i = 0 ; i < passedCards.length ; i++)
		{
			if(passedCards[i].num == 1)
				c1++ ;
			else if(passedCards[i].num == 2)
				c2++ ;
			else if(passedCards[i].num == 3)
				c3++ ;
			else if(passedCards[i].num == 4)
				c4++ ;
			else if(passedCards[i].num == 5)
				c5++ ;
			else if(passedCards[i].num == 6)
				c6++ ;
			else if(passedCards[i].num == 7)
				c7++ ;
			else if(passedCards[i].num == 8)
				c8++ ;
			else if(passedCards[i].num == 9)
				c9++ ;
			else if(passedCards[i].num == 10)
				c10++ ;
			else if(passedCards[i].num == 11)
				c11++ ;
			else if(passedCards[i].num == 12)
				c12++ ;
			else
				c13++ ;
		}
		System.out.printf("\nA : %f  \n",(float)(24-c1)/card.length*100) ;
		System.out.printf("2 : %f  \n",(float)(24-c2)/card.length*100) ;
		System.out.printf("3 : %f  \n",(float)(24-c3)/card.length*100) ;
		System.out.printf("4 : %f  \n",(float)(24-c4)/card.length*100) ;
		System.out.printf("5 : %f  \n",(float)(24-c5)/card.length*100) ;
		System.out.printf("6 : %f  \n",(float)(24-c6)/card.length*100) ;
		System.out.printf("7 : %f  \n",(float)(24-c7)/card.length*100) ;
		System.out.printf("8 : %f  \n",(float)(24-c8)/card.length*100) ;
		System.out.printf("9 : %f  \n",(float)(24-c9)/card.length*100) ;
		System.out.printf("10 : %f  \n",(float)(24-c10)/card.length*100) ;
		System.out.printf("J : %f  \n",(float)(24-c11)/card.length*100) ;
		System.out.printf("Q : %f  \n",(float)(24-c12)/card.length*100) ;
		System.out.printf("K : %f  \n",(float)(24-c13)/card.length*100) ;
		if(YourCount == 0 && YouNeed==0)
		{
			
		}
		else
		{
			if(YourCount == 21)
			{
				System.out.println("EASY MONEY") ;
			}
			else if(YourCount >= 12 )
			{
				float counter ;
				if(YouNeed == 9)
				{
					counter = (float) ((24-c1)+(24-c2)+(24-c3)+(24-c4)+(24-c5)+(24-c6)+(24-c7)+(24-c8)+(24-c9))/card.length*100 ; 
					System.out.printf("Exeis %f pithanotites na mi kaeis \n",counter) ;
				}
				else if(YouNeed == 8)
				{
					counter = (float )((24-c1)+(24-c2)+(24-c3)+(24-c4)+(24-c5)+(24-c6)+(24-c7)+(24-c8))/card.length*100 ; 
					System.out.printf("Exeis %f pithanotites na mi kaeis \n",counter) ;
				}
				else if(YouNeed == 7)
				{
					counter = (float )((24-c1)+(24-c2)+(24-c3)+(24-c4)+(24-c5)+(24-c6)+(24-c7))/card.length*100 ; 
					System.out.printf("Exeis %f pithanotites na mi kaeis \n",counter) ;
				}
				else if(YouNeed == 6)
				{
					counter = (float )((24-c1)+(24-c2)+(24-c3)+(24-c4)+(24-c5)+(24-c6))/card.length*100 ; 
					System.out.printf("Exeis %f pithanotites na mi kaeis \n",counter) ;
				}
				else if(YouNeed == 5)
				{
					counter = (float )((24-c1)+(24-c2)+(24-c3)+(24-c4)+(24-c5))/card.length*100 ; 
					System.out.printf("Exeis %f pithanotites na mi kaeis \n",counter) ;
				}
				else if(YouNeed == 4)
				{
					counter = (float )((24-c1)+(24-c2)+(24-c3)+(24-c4))/card.length*100 ; 
					System.out.printf("Exeis %f pithanotites na mi kaeis \n",counter) ;
				}
				else if(YouNeed == 3)
				{
					counter = (float )((24-c1)+(24-c2)+(24-c3))/card.length*100 ; 
					System.out.printf("Exeis %f pithanotites na mi kaeis \n",counter) ;
				}
				else if(YouNeed == 2)
				{
					counter = (float )((24-c1)+(24-c2))/card.length*100 ; 
					System.out.printf("Exeis %f pithanotites na mi kaeis \n",counter) ;
				}
				else
				{
					counter = (float )(24-c1)/card.length*100 ;
					System.out.printf("Exeis %f pithanotites na mi kaeis \n",counter) ;
				}
			}
			else
			{
				System.out.println("Eisai MALAKAS ??? TRABA XEFTILA") ;
			}
		}
	}
}
